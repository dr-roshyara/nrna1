H3HKP-RECHECK of c46b28ada (paths under CR/scripts).
VERDICT: PASS-WITH-MINOR-FIX - findings 1-6 closed, 7 partly (no end-to-end ledger-hit test); no new crash found; one minor new gap.

Closure
1 CLOSED  r7_universe.py:312 isinstance(source_id, str) before the tuple lookup. Reproducer (list / None / list hit_kind) now returns coded R7-U, no crash.
2 CLOSED  r7_evidence.py ~201 `not isinstance(k, str) or k not in FACT_KINDS`; reproducer now yields a coded "outside the closed fact kinds".
3 CLOSED  r7_evidence.py:117-132 (_good_pair_check, _well_formed_records copy filters pair_evidence_checks) + [PARSE] codes in record_violations. My direct s1_violations reproducers still crash ONLY because they bypass the filter; through E._well_formed_records (the real path, r7_verify:~232 records_by_run) all of: string, int, [1], {"pair_id":[1]}, quote:5, supports list/dict/None, duplicates -> coded failures, no crash (r6.s1_violations_v6 :267-280 only sees filtered dicts; PAIR_SUPPORT lookup with unhashable `supports` is safe).
4 CLOSED  quote_violations isinstance(states, dict) (r7_evidence ~255); read_jsonl (p3b_s5_verify.py:226-247) turns non-object lines into __parse_error__ records, so the "in r" / o.get crash is gone (code-read plus unit tests, not run end to end).
5 CLOSED  _jl/_js catch UnicodeDecodeError and non-object shapes -> MalformedToolArtifact (r7_verify:65-100); _jl_agent decodes per line, coded "not UTF-8 [PARSE]"; read_jsonl same.
6 CLOSED (documented) V29-PENDING P-9..P-11; behaviour unchanged by design.
7 PARTLY  regression tests added for 1-5 (suite 60 -> 65, all OK with your command); still no end-to-end test with a real ledger hit (author-acknowledged gap, rehearsal list).

New-defect checks
 - _jl non-object refusal: only callers are READ-LOG.jsonl and R7-PROVENANCE.jsonl (r7_verify:177, :206), both tool-written one-object-per-line; _js callers (R7-PLAN, INPUT-MANIFESTS, WITNESS-DIGESTS, WITNESS-UNIT-DIGESTS) are all JSON objects (orchestrate:764 writes json.dumps(dict)). No legitimate artifact broken.
 - Shallow copy: dict(x, pair_evidence_checks=...) only when the field is present; copies are used for facts_index, states, s1 inputs only; nothing relies on identity (no `is` / id() use found on records); original recs unchanged for record_violations' own counts. Fine.
 - read_jsonl now binary-mode: lone "\r" no longer splits lines (text mode did); irrelevant for JSON lines. Non-UTF-8 lines get __raw__ "" so `unparsed` (raw text later scanned) carries no bytes of that line; the line is already a SCHEMA failure, so only a hold-out/quarantine scan of undecodable bytes is skipped. MINOR; optionally keep raw.decode("utf-8","replace").
 - read_jsonl is shared by R2-R6 verify paths: it only changes behaviour for lines that previously crashed or were non-objects; no regression seen.
