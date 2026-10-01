# B3 REVIEW (commit 00d4e163a)  S = scripts/p3b_s5_ ; U = r7_universe.py, E = r7_evidence.py, V = r7_verify.py

VERDICT: PASS-WITH-MINOR-FIX (one robustness defect that must be fixed before use; rest minor)
Tests: test_p3b_s5_r7_universe + r7_evidence + r7_reconstruction -> Ran 118 tests, OK.

## Findings
1. MATERIAL - register_violations crashes on an unhashable `kind` (U:`kind in EXECUTION_IMPACT`, ~U:487).
   Reproduced: register_violations({"kind":["x"],...}) and kind={} raise TypeError (dict membership needs a hashable key).
   `kind` is agent-written; this breaks the H3 rule "coded failure, never an exception" (V calls it unguarded at the
   `for r in reg_records` loop). Fix: `isinstance(kind, str) and kind in EXECUTION_IMPACT` (or use tuple/frozenset-of-names
   membership). Add a test with a list-valued kind.
2. MINOR - Annex E exemption is by marks only (U:is_annex_e_object checks author_role + gp.rule + gp.mode, not
   producer_sha256 or full equality with orchestrate.empty_object). Forgery analysis: on a NON-EMPTY label the Annex E
   author_role always fails (V:~250 `L["path"] != "EMPTY"` check runs before the EMPTY `continue`; and if the role is
   present without the matching gp, _common_formats fails too) - OK. On an EMPTY label the object is orchestrator-written
   (orch:667 empty_object; no run dir exists for it, orch:663-666), so agents never write it; a post-assembly tamper would
   still have to pass r6 empty_violations_v6 + empty_violations, but not byte-equality. Fix (optional): in verify_r7, for
   EMPTY labels compare the object to the regenerated EMPTY-OBJECT v1.
3. MINOR - echo of agent-written names in failure strings: U:_seg(dim)/_seg(fld) put agent key names (absence dimension,
   status_basis field, 60 chars) into R7-U text; register_violations echoes agent `working_label` and `rs_id[:40]`;
   pre-existing pattern (`target_label[:40]`, fact_id!r). All F go through Sanitizer (verify.py:1158) before persistence,
   so no leak found, but the stricter reading of check 8 is not met. Fix: report an index/count (e.g. status_basis entry #n)
   or confirm that Sanitizer covers key names, not just S-ids and labels. All other new strings echo counts (len(set-...))
   or fixed text; enum failures echo no value; `{kind}` echoes only a member of EXECUTION_IMPACT, `ck['supports']` only YES/NO.
4. MINOR - U:_closed on timeline `states` and p3b_s5_verify.py:634 are consistent; but `supplied_by` closure covers only
   absences.<dim>.supplied_by when `a` is a dict; non-dict `states`/elements are skipped silently (already failed by G-05
   / typing). No gap found - noted only so the owner knows the closure is per-dict-element.

## Check-by-check
1 Enums - all match rev3: SEED_TOPICS 17 = the table rows 822-843 incl. VERDICT-EVIDENCE-CONFLICT (U:~323); PROPOSED:\S+
  (rev3 845); CLAIM_TYPES 5 (rev3 994); EXTERNAL_CORRESPONDENCE 4 (rev3 1128); EXECUTION_IMPACT: SUGGESTION-* {NONE,
  DEFER-TO-P4+, AFFECTS-METHOD} (rev3 912), METHODOLOGICAL-DEFICIENCY {NONE, AFFECTS-CURRENT-BATCH, AFFECTS-METHOD} (rev3 929);
  REG_EPISTEMIC 6 (RESEARCH-OBSERVATION, DOMAIN-INTERPRETATION, EXTERNAL-THEORY-COMPARISON, RESEARCH-SUGGESTION, HYPOTHESIS,
  THEORY-CANDIDATE; rev3 359-361, 594, 1347); TRACK_TAGS 4 (rev3 1254-1255); FINDINGS = r6.FINDINGS (DEFINES/MENTIONS/NONE);
  BIRTH_KINDS = r6.KINDS (5 lower-case). Nothing invented or missing. VERIFIED_FIELDS/ROW-0/3/4 follow the row 31a text.
2 Closures (7a) - sets in U:~305-317 and E:~26-30 equal the row-7a lists; superseded_by_sources left {source_id, position}
  (stated deviation, justified); REG top level open (7b) - `register_violations` never closes it. Annex E object passes
  (is_annex_e_object + analysis_date format) and orchestrator tests are in the 118. Frozen Annex E untouched (only imported
  lazily; orchestrate.py not in the diff). Nothing closed that 7a omits except FRR record/fact/pair-check which 7a lists.
3 Annex E exemption - see finding 2. Forgery on non-EMPTY label fails; EMPTY label is never agent-written.
4 Duplicate keys (row 8) - V:_jl_agent (FRR, R7 file only) and verify.py:read_jsonl(no_dup=rev7) - R2-R6 call
  read_jsonl with default no_dup=False -> json.loads last-wins unchanged. Hook is nested (object_pairs_hook), line dropped
  and coded [PARSE]. READ-LOG (tool-written) intentionally unchanged. HistoricalIsolation: no other reader touched.
5 anchored() - non-str/blank now False. Callers E:160 (fact _anchored), E:227, E:233, E:300 (quote_violations). Previously
  a non-string quote raised AttributeError (now a failure); a whitespace-only quote could match whitespace in a witnessed
  page (now fails: whitespace is not evidence). No failure becomes a pass. derived_edge_class: stricter only toward
  R1-STRUCTURAL (which then needs a row source) - correct per B2 item 3.
6 Row 37 - E:233 anchors the pair-check quote on contents[sid] and witnessed_intervals(reads, run, sid) of the owning run:
  correct. Only YES/NO need a quote; NOT-DETERMINABLE is exempt (also quote may be None via _good_pair_check). Malformed
  entries are dropped earlier ([PARSE]) so set(ck) cannot crash.
7 Satisfiability - analysis_date/research_time are format-only (any valid date/ISO datetime): satisfiable. topics seed is in
  rev3 §13.3, which is the agent contract, and PROPOSED:<NAME> is the escape. derived_from_records regex uses <B>-R7:<B>:<n>
  matching the assembled records (verify_r7 passes run=f"{batch}-R7"); an agent cannot know the final id form before assembly
  unless the contract says so - confirm the contract text names rs_id as assembled, else cross-record refs are unsatisfiable.
  execution_impact required for SUGGESTION-*/METH-DEF: the contract (rev3 912, 929) makes it a field - satisfiable.
8 Sanitization - see finding 3.
Other: B2 items (testpass in_frame gate, later_dropped rename, edge quote type) verified in the diff and tests.
