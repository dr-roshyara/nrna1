#!/usr/bin/env python3
"""R7 bounded context EVIDENCE — "what source bytes were observed and cited?" (frozen addendum v2.3 §6, W6; HD-5).

Coverage and reading state are derived from WITNESSED corpus-reader reads only (never from the agent READ-LOG, never from
input reads). A fact is evidence only if its quote occurs in the resolver bytes AT A BYTE OFFSET inside a page witnessed
by the fact's owning run (byte-contiguous pages of the same run merge; only the N-WS normalization, with an offset map,
is permitted). Every verifier-enumerated claim must resolve claim → fact → record → witnessed bytes. W6 reconciles the
agent READ-LOG against the witness. Verifier resolver reads here are integrity checks only; they create no Evidence
object. Depends on Witness and Universe (read-only). Failure strings are tagged "R7-E". Semantic entailment (does the
quote SUPPORT the claim?) is outside this context and remains a human-review boundary.
"""
import collections
import importlib.util
import os
import sys

_HERE = os.path.dirname(os.path.abspath(__file__))
_s = importlib.util.spec_from_file_location("p3b_s5_r7_universe", os.path.join(_HERE, "p3b_s5_r7_universe.py"))
U = importlib.util.module_from_spec(_s)
_s.loader.exec_module(U)
r5 = U.r5
if _HERE not in sys.path:
    sys.path.insert(0, _HERE)
import p3b_s5_r7_counters as EVC  # noqa: E402  (one shared instance: report `evaluated`, G-LOG-0110 H4)

READING_STATES = r5.READING_STATES
# C2 (G-LOG-0110/0111; H2 step 6): the fact kinds with their fields and the closed FRR element key sets are LOADED
# from the R7 addendum §3.5 annex (U.ANNEX_BOUND names the rows: FRR · facts[*].kind with FRR · facts[*].<kind field>,
# FRR · (record), FRR · facts[*], FRR · pair_evidence_checks[*]).
FACT_KINDS = U.ANNEX_VALUES["FACT_KINDS"]
# v2.9 G1.5 rows 7a / 31c (CONTRACT-WINS, G-LOG-0111): the closed FRR element key sets and the fact enums
RECORD_KEYS = U.ANNEX_VALUES["RECORD_KEYS"]
FACT_BASE_KEYS = U.ANNEX_VALUES["FACT_BASE_KEYS"]
PAIR_CHECK_KEYS = U.ANNEX_VALUES["PAIR_CHECK_KEYS"]
# kept (shared with R6 / the `births` keys), equality-tested against FRR · facts[*].finding / .birth_kind (C2)
FINDINGS = U.r6.FINDINGS                            # DEFINES / MENTIONS / NONE (R7 addendum §3.3 ABSENCE; R6 P)
BIRTH_KINDS = tuple(U.KINDS)                        # the five lower-case `births` keys
WS = frozenset("\t\n\r ")


# ---------------------------------------------------------------- coverage from the witness
def coverage(reads):
    """{(run, sid): {have: set(pages), n, complete}} from witnessed, recomputation-verified corpus-reader reads."""
    out = {}
    for e in reads:
        if e.get("kind") != "read" or not e.get("verified"):
            continue
        k = (e["run"], e["source_id"])
        c = out.setdefault(k, {"have": set(), "n": e.get("n_pages")})
        c["have"].add(e["page"])
    for c in out.values():
        c["complete"] = bool(c["n"]) and c["have"] == set(range(1, c["n"] + 1))
    return out


def witnessed_intervals(reads, run, sid):
    """Byte intervals of pages of `sid` witnessed by `run`, merged only across byte-contiguous pages."""
    iv = sorted((e["byte_start"], e["byte_end"]) for e in reads
                if e.get("kind") == "read" and e.get("verified", True) and e["run"] == run and e["source_id"] == sid)
    merged = []
    for a, b in iv:
        if merged and merged[-1][1] == a:
            merged[-1] = (merged[-1][0], b)
        elif not merged or a > merged[-1][1]:
            merged.append((a, b))
        else:
            merged[-1] = (merged[-1][0], max(merged[-1][1], b))
    return merged


def _inside(a, b, intervals):
    return any(x <= a and b <= y for x, y in intervals)


def _nws(raw):
    """N-WS: every maximal run of ASCII whitespace → one space, with a map normalized-char index → original byte offset."""
    text = raw.decode("utf-8", errors="strict")
    out, offs, pos, prev_ws = [], [], 0, False
    for ch in text:
        n = len(ch.encode("utf-8"))
        if ch in WS:
            if not prev_ws:
                out.append(" ")
                offs.append((pos, pos + n))
            else:
                offs[-1] = (offs[-1][0], pos + n)
            prev_ws = True
        else:
            out.append(ch)
            offs.append((pos, pos + n))
            prev_ws = False
        pos += n
    return "".join(out), offs


def anchored(quote, raw, intervals):
    """∃ i: bytes[i:i+|q|] = q ∧ [i, i+|q|) ⊆ witnessed intervals — or the same under N-WS via its offset map.
    B3 (B2 review item 3, G-LOG-0111): a non-string or empty / whitespace-only quote is never anchored (False, never an
    exception)."""
    if not isinstance(quote, str) or not quote.strip() or raw is None or not intervals:
        return False
    q = quote.encode("utf-8")
    i = raw.find(q)
    while i != -1:
        if _inside(i, i + len(q), intervals):
            return True
        i = raw.find(q, i + 1)
    try:
        norm, offs = _nws(raw)
    except UnicodeDecodeError:
        return False
    nq = _nws(q)[0]
    j = norm.find(nq)
    while j != -1 and nq:
        a, b = offs[j][0], offs[j + len(nq) - 1][1]
        if _inside(a, b, intervals):
            return True
        j = norm.find(nq, j + 1)
    return False


# ---------------------------------------------------------------- records and facts
def _hashable(v):
    try:
        hash(v)
        return True
    except TypeError:
        return False


def _good_pair_check(ck):
    return isinstance(ck, dict) and isinstance(ck.get("pair_id"), str) and isinstance(ck.get("quote", ""), (str, type(None)))


def _well_formed_records(recs):
    """H3 parse robustness (G-LOG-0110): only object records with a hashable source_id; their pair_evidence_checks
    reduced to well-formed entries (a shallow copy; record_violations reports the dropped ones as [PARSE])."""
    out = []
    for x in recs or []:
        if not (isinstance(x, dict) and _hashable(x.get("source_id"))):
            continue
        pc = x.get("pair_evidence_checks")
        if pc is not None:
            x = dict(x, pair_evidence_checks=[ck for ck in pc if _good_pair_check(ck)] if isinstance(pc, list) else [])
        out.append(x)
    return out


def _well_formed_facts(x):
    facts = x.get("facts")
    if not isinstance(facts, list):
        return []
    return [f for f in facts if isinstance(f, dict) and _hashable(f.get("fact_id"))]


def facts_index(records_by_run, contents, reads):
    """{(run, sid, fact_id): fact + {_anchored}}; anchoring uses only this run's witnessed reader pages. Malformed
    records or facts are skipped here (record_violations reports them as [PARSE])."""
    idx = {}
    for run, recs in records_by_run.items():
        for r in _well_formed_records(recs):
            sid = r.get("source_id")
            iv = witnessed_intervals(reads, run, sid)
            for f in _well_formed_facts(r):
                g = dict(f)
                g["_anchored"] = anchored(f.get("quote"), contents.get(sid), iv)
                g["source_id"] = sid
                idx[(run, sid, f.get("fact_id"))] = g
    return idx


def record_violations(run, permitted, recs, cov, contents, reads):
    F = []
    for i, x in enumerate(recs or []):                         # H3 parse robustness: coded failures, never exceptions
        if not isinstance(x, dict):
            F.append(f"R7-E {run}: file-reading record {i} is not a JSON object [PARSE]")
        elif not _hashable(x.get("source_id")):
            F.append(f"R7-E {run}: file-reading record {i} has a non-scalar source_id [PARSE]")
        else:
            if x.get("facts") is not None and not isinstance(x.get("facts"), list):
                F.append(f"R7-E {run} {x.get('source_id')}: facts is not a list [PARSE]")
            for j, f in enumerate(x.get("facts") if isinstance(x.get("facts"), list) else []):
                if not isinstance(f, dict):
                    F.append(f"R7-E {run} {x.get('source_id')}: fact {j} is not a JSON object [PARSE]")
                elif not _hashable(f.get("fact_id")):
                    F.append(f"R7-E {run} {x.get('source_id')}: fact {j} has a non-scalar fact_id [PARSE]")
            pc = x.get("pair_evidence_checks")
            if pc is not None and not isinstance(pc, list):
                F.append(f"R7-E {run} {x.get('source_id')}: pair_evidence_checks is not a list [PARSE]")
            for j, ck in enumerate(pc if isinstance(pc, list) else []):
                if not _good_pair_check(ck):
                    F.append(f"R7-E {run} {x.get('source_id')}: pair check {j} is malformed (object with a string "
                             f"pair_id and quote required) [PARSE]")
    recs = _well_formed_records(recs)
    seen = collections.Counter(x.get("source_id") for x in recs)
    if set(seen) != set(permitted) or any(n != 1 for n in seen.values()):
        F.append(f"R7-E {run}: file-reading records ≠ exactly one per permitted file")
    for x in recs:
        EVC.add("E.reading_records")
        sid = x.get("source_id")
        c = cov.get((run, sid))
        st = x.get("reading_state")
        if st not in READING_STATES:
            F.append(f"R7-E {run} {sid}: reading_state {st!r} off-scale")
        if st == "WHOLE-FILE" and not (c and c["complete"]):
            F.append(f"R7-E {run} {sid}: WHOLE-FILE without complete witnessed coverage in the owning run")
        # H1(a) (G-LOG-0110): no agent-attested ack tokens. ACK = f(page_sha) is checked on the reader trailer (W3);
        # WHOLE-FILE rests on the witnessed coverage above.
        if set(x) - RECORD_KEYS:                                       # v2.9 G1.5 row 7a: closed record
            F.append(f"R7-E {run} {sid}: file-reading record: {len(set(x) - RECORD_KEYS)} unknown key(s) in a closed "
                     f"element (row 7a)")
        facts = _well_formed_facts(x)
        ids = collections.Counter(f.get("fact_id") for f in facts)
        if any(n > 1 for n in ids.values()) or None in ids:
            F.append(f"R7-E {run} {sid}: missing or duplicate fact_id")
        iv = witnessed_intervals(reads, run, sid)
        for f in facts:
            EVC.add("E.facts")
            k = f.get("kind")
            if not isinstance(k, str) or k not in FACT_KINDS:
                F.append(f"R7-E {run} {sid} fact {f.get('fact_id')!r}: kind {k!r} outside the closed fact kinds")
                continue
            extra = set(f) - FACT_BASE_KEYS - set(FACT_KINDS[k])           # row 7a: {fact_id, kind, quote} ∪ kind fields
            if extra:
                F.append(f"R7-E {run} {sid} fact {f.get('fact_id')!r}: {len(extra)} unknown key(s) in a closed element "
                         f"of kind {k} (row 7a)")
            if any(not f.get(fld) for fld in FACT_KINDS[k]):
                F.append(f"R7-E {run} {sid} fact {f.get('fact_id')!r}: missing field(s)")
            elif k == "ABSENCE" and f.get("finding") not in FINDINGS:        # row 31c
                F.append(f"R7-E {run} {sid} fact {f.get('fact_id')!r}: finding outside {{DEFINES, MENTIONS, NONE}} "
                         f"(row 31c)")
            elif k == "BIRTH" and f.get("birth_kind") not in BIRTH_KINDS:    # row 31c
                F.append(f"R7-E {run} {sid} fact {f.get('fact_id')!r}: birth_kind outside the five lower-case kinds "
                         f"(row 31c)")
            EVC.add("E.anchor.fact")
            if not anchored(f.get("quote"), contents.get(sid), iv):
                F.append(f"R7-E {run} {sid} fact {f.get('fact_id')!r}: quote not anchored on a page witnessed by the owning run")
        for j, ck in enumerate(x.get("pair_evidence_checks") or []):        # well-formed checks only (see above)
            if set(ck) - PAIR_CHECK_KEYS:                                    # row 7a: closed pair check
                F.append(f"R7-E {run} {sid}: pair check {j}: {len(set(ck) - PAIR_CHECK_KEYS)} unknown key(s) in a "
                         f"closed element (row 7a)")
            if ck.get("supports") in ("YES", "NO"):                                                       # row 37
                EVC.add("E.anchor.pair_check")
                if not anchored(ck.get("quote"), contents.get(sid), iv):
                    F.append(f"R7-E {run} {sid}: pair check {j} {ck['supports']} quote not anchored on a page witnessed "
                             f"by the owning run (row 37)")
    return F


# Precedence order. RUN-NOT-READING is kept for the frozen precedence text but is unreachable in the search form: only
# reading-run facts are indexed and searched (H1C-REVIEW finding 2).
CLAIM_CODES = ("RUN-NOT-READING", "NO-FACT-OF-KIND", "FIELD-MISMATCH", "UNANCHORED", "NOT-WHOLE")


def claim_violations(claims, idx, states, cov, reading_runs, label, matches=None):
    """H1(c) (G-LOG-0110): every enumerated claim resolves to ≥1 qualifying fact, found by the verifier itself (no
    agent-authored claim map): a fact of the claim's kind at the claim's source, in a reading run of the label, with the
    claim's fields, anchored on that run's witnessed bytes, whole-file where required. A failing claim reports the
    highest-precedence code over its candidates (CLAIM_CODES order = the evaluation order) and the number of candidates
    (facts of the claim's kind at its source) examined. The minimal qualifying (run, source, fact_id) under the
    canonical-JSON order is written to `matches[claim id]` for audit."""
    F = []
    for cl in claims:
        EVC.add_claim(cl["id"])
        sid = cl["source"]
        cands = sorted(((r, s, fid) for (r, s, fid), f in idx.items()
                        if r in reading_runs and s == sid and f.get("kind") == cl["kind"]), key=lambda k: U.canon(list(k)))
        best, codes = None, set()
        for run, s, fid in cands:
            f = idx[(run, s, fid)]
            if any(f.get(k) != v for k, v in cl["fields"].items()):
                codes.add("FIELD-MISMATCH")
            elif not f.get("_anchored"):
                codes.add("UNANCHORED")
            elif cl["whole"] and not (states.get(sid) == "WHOLE-FILE" and (cov.get((run, sid)) or {}).get("complete")):
                codes.add("NOT-WHOLE")
            else:
                best = [run, s, fid]
                break
        if best is not None:
            if matches is not None:
                matches[cl["id"]] = best
            continue
        code = next(c for c in CLAIM_CODES if c in codes) if codes else "NO-FACT-OF-KIND"
        F.append(f"R7-E {label}: claim {cl['id']} has no valid evidence path (claim → fact → record → witnessed bytes) "
                 f"[{code}; candidates={len(cands)}]")
    return F


def _seq(v):
    return v if isinstance(v, list) else []


def _map(v):
    return v if isinstance(v, dict) else {}


def quote_locations(obj):
    """The six object-level QUOTE locations, in order: [(path, source_id, quote, where)]. One enumeration for the
    anchoring check (quote_violations) and the anchored-quote exemption (anchored_quote_paths; G1.5 rows 11, 11b).
    Malformed shapes yield nothing (never an exception)."""
    qs = []
    for i, p in enumerate(_seq(obj.get("timeline"))):
        if isinstance(p, dict) and isinstance(p.get("states"), dict) and p["states"].get("quote"):
            qs.append((("timeline", i, "states", "quote"), p.get("source_id"), p["states"]["quote"], "timeline"))
    for dim, a in _map(obj.get("absences")).items():
        sb = a.get("supplied_by") if isinstance(a, dict) else None
        if isinstance(sb, dict) and sb.get("quote") and a.get("resolution") == "FOUND":
            qs.append((("absences", dim, "supplied_by", "quote"), sb.get("source_id"), sb["quote"], f"absences.{dim}"))
    for i, e in enumerate(_seq(obj.get("dependency_edges"))):
        if isinstance(e, dict) and e.get("quote"):
            qs.append((("dependency_edges", i, "quote"), e.get("source_id"), e["quote"], "dependency_edges"))
    for key in ("d4", "d5"):
        for i, e in enumerate(_seq(_map(obj.get("semantic_evidence")).get(key))):
            if isinstance(e, dict):
                qs.append((("semantic_evidence", key, i, "quote"), e.get("source_id"), e.get("quote"),
                           f"semantic_evidence.{key}"))
    for i, e in enumerate(_seq(obj.get("census_reading_disagreements"))):
        if isinstance(e, dict) and e.get("quote"):
            qs.append((("census_reading_disagreements", i, "quote"), e.get("source_id"), e["quote"],
                       "census_reading_disagreements"))
    return qs


def anchored_quote_paths(obj, contents, reads, reading_runs):
    """v2.9 G1.5 rows 11 / 11b (CONTRACT-WINS, G-LOG-0111): the paths of the values at the six anchored quote locations
    whose quote this context's anchoring ACCEPTS (bytes witnessed by a reading run of the label, as quote_violations).
    Only these values are exempt from the layer-A pointer-phrase and register-statement tests (S3, G-12)."""
    locs = [(path, sid, q) for path, sid, q, _ in quote_locations(obj) if isinstance(sid, str) and isinstance(q, str)]
    EVC.add("E.layer_a_quote_locations", len(locs))
    out = {path for path, sid, q in locs
           if any(anchored(q, contents.get(sid), witnessed_intervals(reads, r, sid)) for r in reading_runs)}
    EVC.add("E.layer_a_quotes_anchored", len(out))
    return out


def location_paths(obj):
    """B4 review finding 1: every anchored-location path holding a string quote — the set whose anchoring is OPEN when
    the witness is undetermined (W = U)."""
    out = {path for path, sid, q, _ in quote_locations(obj) if isinstance(sid, str) and isinstance(q, str)}
    EVC.add("E.layer_a_quotes_open", len(out))
    return out


def quote_violations(obj, contents, reads, reading_runs):
    """Object-level QUOTE locations must be anchored on bytes witnessed by a reading run of the label."""
    F, lab = [], obj.get("working_label")
    qs = [(sid, q, where) for _, sid, q, where in quote_locations(obj)]
    for sid, q, where in qs:
        EVC.add("E.anchor.object_quote")
        if not any(anchored(q, contents.get(sid), witnessed_intervals(reads, r, sid)) for r in reading_runs):
            F.append(f"R7-E {lab}: {where} quote for {sid} is not anchored on witnessed bytes")
    return F


def reading_rule_violations(obj, states, claims, decided_false_hit=frozenset()):
    """Whole-file claims need WHOLE-FILE sources; every non-WHOLE-FILE required file needs a CONTRACT-DEVIATION
    escalation naming it (carried over from R6). v2.6-DC3: a CONFORMING file decided FALSE-HIT needs none (its decision
    record is the justification)."""
    lab = obj.get("working_label")
    EVC.add("E.reading_states", len(states))
    F = [f"R7-E {lab}: {c['id']} requires whole-file evidence but {c['source']} is {states.get(c['source'])}"
         for c in claims if c["whole"] and states.get(c["source"]) not in (None, "WHOLE-FILE")]
    cd = {m for e in obj.get("escalations") or [] if isinstance(e, dict) and e.get("reason") == "CONTRACT-DEVIATION"
          for m in U.SID.findall(str(e.get("detail") or ""))}
    F += [f"R7-E {lab}: {s} is {st} without a CONTRACT-DEVIATION escalation naming it"
          for s, st in sorted(states.items()) if st != "WHOLE-FILE" and s not in cd and s not in decided_false_hit]
    return F


def binary_decision_violations(obj, decided, states, reads, reading_runs, claims, stage2_files=None):
    """v2.6-DC3 B-form (G-LOG-0099): each decided binary of the label (from the frozen plan) must be never read, have a
    NOT-CONSUMED record, not be a claim source, and be disposed exactly as decided — FALSE-HIT: method BINARY-DECIDED and
    every dimension FALSE-HIT; NOT-CONSUMED-ESCALATED: that method, every dimension ESCALATED, and a CONTRACT-DEVIATION
    escalation naming the file. -> (failures, conforming files, conforming FALSE-HIT files)."""
    lab, F, ok, ok_fh = obj.get("working_label"), [], set(), set()
    cd = {m for e in obj.get("escalations") or [] if isinstance(e, dict) and e.get("reason") == "CONTRACT-DEVIATION"
          for m in U.SID.findall(str(e.get("detail") or ""))}
    cited = {c["source"] for c in claims}
    for s, dec in sorted(decided.items()):
        EVC.add("E.binary_decisions")
        bad = []
        if any(r.get("source_id") == s and r.get("run") in reading_runs for r in reads):
            bad.append("read although decided")
        if states.get(s) != "NOT-CONSUMED":
            bad.append(f"record state {states.get(s)!r} ≠ NOT-CONSUMED")
        if s in cited:
            bad.append("cited as a claim source")
        ds = [d for d in obj.get("stage2_dispositions") or [] if isinstance(d, dict) and d.get("source_id") == s]
        if not ds and (stage2_files is None or s in stage2_files):   # AF-1: a row-only decided file has no hit to dispose
            bad.append("no disposition")
        want_m, want_v = ((U.BINARY_DECIDED_METHOD, "FALSE-HIT") if dec == "FALSE-HIT"
                          else ("NOT-CONSUMED-ESCALATED", "ESCALATED"))
        for d in ds:
            vals = set((d.get("by_dimension") or {}).values())
            if d.get("method") != want_m or not vals or vals != {want_v}:
                bad.append(f"disposition {d.get('method')!r}/{sorted(vals)} ≠ {want_m}/{want_v}")
        if dec == "NOT-CONSUMED-ESCALATED" and s not in cd:
            bad.append("no CONTRACT-DEVIATION escalation naming it")
        if bad:
            F.append(f"R7-E {lab}: binary decision {dec} for {s} not honoured: {'; '.join(sorted(set(bad)))}")
        else:
            ok.add(s)
            if dec == "FALSE-HIT":
                ok_fh.add(s)
    return F, ok, ok_fh


def census_violations(obj, states, cov, idx, reading_runs, decided_false_hit=frozenset()):
    F, lab = [], obj.get("working_label")
    for dim, a in (obj.get("absences") or {}).items():
        if isinstance(a, dict) and str(a.get("resolution")).startswith("GENUINELY-UNDEFINED"):
            EVC.add("E.census_absences")
            incomplete = [s for s, st in states.items() if st != "WHOLE-FILE" and s not in decided_false_hit]
            if incomplete:
                F.append(f"R7-E {lab}: absences.{dim} GENUINELY-UNDEFINED with an incomplete census ({len(incomplete)} file(s))")
            if any(f.get("kind") == "ABSENCE" and f.get("dimension") == dim and f.get("finding") == "DEFINES"
                   for (run, _, _), f in idx.items() if run in reading_runs):
                F.append(f"R7-E {lab}: absences.{dim} GENUINELY-UNDEFINED although a witnessed fact DEFINES it")
    return F


def rejected_by_violations(obj, states, cov, reading_runs):
    """v2.9 G1.5 row 19 (INV R-2; registry `whole = yes`): a DIRECT check, independent of the point's class and of
    claim enumeration — each timeline_summary.rejected_by member's source has reading state WHOLE-FILE and complete
    witnessed coverage in a reading run of the label."""
    F, lab = [], obj.get("working_label")
    ts_ = obj.get("timeline_summary") if isinstance(obj.get("timeline_summary"), dict) else {}
    rb = ts_.get("rejected_by") if isinstance(ts_.get("rejected_by"), list) else []
    for s in dict.fromkeys(x for x in rb if isinstance(x, str)):
        EVC.add("E.rejected_by")
        if not (states.get(s) == "WHOLE-FILE" and any((cov.get((r, s)) or {}).get("complete") for r in reading_runs)):
            F.append(f"R7-E {lab}: rejected_by member {s} lacks WHOLE-FILE with complete witnessed coverage (row 19, INV R-2)")
    return F


# ---------------------------------------------------------------- W6: READ-LOG reconciliation
def readlog_violations(witness_reads, readlog_entries, witness_refusals):
    w = collections.Counter((e["run"], e["source_id"], e["page"], e["page_sha256"]) for e in witness_reads
                            if e.get("kind") == "read")
    lg = collections.Counter((x.get("run_id"), (x.get("source_ids") or [None])[0], (x.get("page") or {}).get("page"),
                              (x.get("page") or {}).get("page_sha256"))
                             for x in readlog_entries if not x.get("refused") and isinstance(x.get("page"), dict))
    EVC.add("E.w6_witnessed_reads", sum(w.values()))
    EVC.add("E.w6_readlog_entries", len(readlog_entries))
    F = [f"R7-E W6: witnessed read missing from READ-LOG: {k[0]} {k[1]} p{k[2]}" for k in sorted((w - lg).keys(), key=str)]
    F += [f"R7-E W6: READ-LOG read with no witnessed call: {k[0]} {k[1]} p{k[2]}" for k in sorted((lg - w).keys(), key=str)]
    lref = sum(1 for x in readlog_entries if x.get("refused"))
    if lref != witness_refusals:
        F.append(f"R7-E W6: refused calls in READ-LOG ({lref}) ≠ witnessed refusals ({witness_refusals})")
    return F
